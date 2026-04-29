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

export function BotReferralLevelEditModal({
                                              showForm,
                                              closeAction,
                                              updateAction,
                                              requirements,
                                              referralLevels,
                                              tags,
                                              steps,
                                              editedLevel
                                          }) {

    const [level, setLevel] = useState(editedLevel.ids.level_id)
    const [requirement, setRequirement] = useState(editedLevel.ids.requirement_id)
    const [notification, setNotification] = useState(editedLevel.ids.notification_id)
    const [putTag, setPutTag] = useState(editedLevel.ids.set_tag_id)
    const [manualLevel, setManualLevel] = useState(editedLevel.manualLevel)
    const [reward, setReward] = useState(editedLevel.reward)
    const [countReferral, setCountReferral] = useState(editedLevel.countReferral)
    const [amountDeposit, setAmountDeposit] = useState(editedLevel.depositAmount)
    const [existTag, setExistTag] = useState(editedLevel.ids.getting_tag_id)

    return <Modal show={showForm} onHide={closeAction}>
        <Modal.Header closeButton>
            <Modal.Title>Редактировать уровень</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="name">Уровень</label>
                <Select className={'form-control'}
                        onChange={(e) => setLevel(parseInt(e.target.value, 10))}>
                    <option key={-1} value={-1}></option>
                    {
                        referralLevels.map((item, index) => {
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
                <label htmlFor="name">Условие открытия</label>
                <Select className={'form-control'}
                        onChange={(e) => setRequirement(parseInt(e.target.value, 10))}>
                    {
                        requirements.map((item, index) => {
                            if (item.id === requirement) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Уведомление при открытии уровня</label>
                <Select className={'form-control'}
                        onChange={(e) => setNotification(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        steps.map((item, index) => {
                            if (item.id === notification) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Установить тег при открытии уровня</label>
                <Select className={'form-control'}
                        onChange={(e) => setPutTag(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {


                        tags.map((item, index) => {
                            if (item.id === putTag) {
                                return <option key={item.id} value={item.id} selected={true}>{item.name}</option>
                            } else {
                                return <option key={item.id} value={item.id}>{item.name}</option>
                            }
                        })
                    }
                </Select>
            </FormGroup>
            <FormGroup>
                <label htmlFor="manualLevel">Ручной перевод на уровень</label>
                <br></br>
                <input type="checkbox" id="manualLevel" checked={manualLevel}
                       onChange={(e) => setManualLevel(e.target.checked)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="rewardLevel">Вознаграждение для открытия уровня</label>
                <input type="number" id="rewardLevel" value={reward}
                       onChange={(e) => setReward(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="referralCount">Количество рефераллов для открытия уровня</label>
                <input type="number" id="referralCount" value={countReferral}
                       onChange={(e) => setCountReferral(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="amountDeposit">Сумма депозита</label>
                <input type="number" id="amountDeposit" value={amountDeposit}
                       onChange={(e) => setAmountDeposit(e.target.value)}
                />
            </FormGroup>
            <FormGroup>
                <label htmlFor="name">Наличие тега для открытия уровня</label>
                <Select className={'form-control'}
                        onChange={(e) => setExistTag(parseInt(e.target.value, 10))}>
                    <option key={-1} value={null}></option>
                    {
                        tags.map((item, index) => {
                            if (item.id === existTag) {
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
            <Button variant="primary" onClick={() => updateAction(
                editedLevel.id,
                level,
                requirement,
                notification,
                putTag,
                manualLevel,
                reward,
                countReferral,
                amountDeposit,
                existTag
            )}>
                Обновить
            </Button>
        </Modal.Footer>
    </Modal>;
}