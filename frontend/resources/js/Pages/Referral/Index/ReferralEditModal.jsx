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

const Checkbox = styled.select.attrs({as: 'checkbox'})``

export function ReferralActionEditModal({bots, referralSystem, showForm, closeAction, updateAction}) {

    const [name, setName] = useState(referralSystem.name)
    const [referralSub, setReferralSub] = useState(referralSystem.referral_sub)
    const [botId, setBotId] = useState(referralSystem.bot_id);
    const [enable, setEnable] = useState(referralSystem.enable);

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Редактировать реферальную систему</Modal.Title>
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
                <label htmlFor="name">Включена</label>
                <input type="checkbox" checked={enable} onChange={e => setEnable(e.target.checked)}/>
            </FormGroup>
            <FormGroup>
                <label className="form-label" htmlFor="inputToken">Бот</label>
                <Select className={'form-control'}
                        onChange={(e) => setBotId(parseInt(e.target.value, 10))}
                        required={true}>
                    {
                        bots.map((item, index) => {
                            if (item.id === botId) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => updateAction(name, referralSub, botId, enable)}>
                Обновить
            </Button>
        </Modal.Footer>
    </Modal>;
}