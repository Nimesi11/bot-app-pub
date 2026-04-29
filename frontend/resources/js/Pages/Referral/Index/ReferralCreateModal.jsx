import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
    margin-bottom: 6px;
`
const Select = styled.select.attrs({as: 'select'})``

export function ReferralActionCreateModal({bots, showForm, closeAction, createAction}) {

    const [name, setName] = useState('')
    const [referralSub, setReferralSub] = useState('')
    const [botId, setBotId] = useState(-1);

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Добавить реферальную систему</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Название</label>
                <input type="text" className="form-control" id="name" name="name"
                       value={name} onChange={e => setName(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Саб для рефералов</label>
                <input type="text" className="form-control" id="name" name="name"
                       value={referralSub} onChange={e => setReferralSub(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label className="form-label" htmlFor="inputToken">Бот</label>
                <Select className={'form-control'}
                        onChange={(e) => setBotId(parseInt(e.target.value, 10))}
                        required={true}>
                    <option key={'-1'} value={-1}></option>
                    {
                        bots.map((item, index) => {
                            return <option key={item.id} value={item.id}>{item.name}</option>
                        })
                    }
                </Select>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => createAction(name, referralSub, botId)}>
                Добавить
            </Button>
        </Modal.Footer>
    </Modal>;
}