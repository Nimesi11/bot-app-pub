import {useState} from "react";
import Modal from "react-bootstrap/Modal";
import {Button} from "react-bootstrap";
import styled from "styled-components";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
    margin-bottom: 6px;
`
const Select = styled.select.attrs({as: 'select'})``

export function BotReferralEditModal({
                                         showForm,
                                         closeAction,
                                         updateAction,
                                         editItem,
                                         levels,
                                         types,
                                     }) {
    const [level, setLevel] = useState(editItem.ids.referral_level_id)
    const [type, setType] = useState(editItem.ids.referral_reward_type_id)
    const [value, setValue] = useState(editItem.value)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Редактировать</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <h5>{editItem.actionName}</h5>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Уровень</label>
                <Select className={'form-control'}
                        onChange={(e) => setLevel(parseInt(e.target.value, 10))}>
                    {
                        levels.map((item, index) => {
                            if (item.id === level) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Тип</label>
                <Select className={'form-control'}
                        onChange={(e) => setType(parseInt(e.target.value, 10))}>
                    {
                        types.map((item, index) => {
                            if (item.id === type) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Вознаграждение</label>
                <input type="number" id="rewardLevel" value={value}
                       onChange={(e) => setValue(e.target.value)}
                />
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeAction}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => updateAction(
                editItem.id,
                level,
                type,
                value
            )}>
                Обновить
            </Button>
        </Modal.Footer>
    </Modal>;
}